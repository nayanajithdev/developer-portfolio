[void][Reflection.Assembly]::LoadWithPartialName('System.Drawing')

$sourcePath = Join-Path $PSScriptRoot '..\assets\images\me.png'
$outputPath = Join-Path $PSScriptRoot '..\assets\images\me-cutout.png'

$code = @"
using System;
using System.Collections.Generic;
using System.Drawing;
using System.Drawing.Imaging;

public static class BackgroundRemoval
{
    public static void Process(string inputPath, string outputPath)
    {
        using (var source = new Bitmap(inputPath))
        using (var bitmap = new Bitmap(source.Width, source.Height, PixelFormat.Format32bppArgb))
        {
            using (var graphics = Graphics.FromImage(bitmap))
            {
                graphics.DrawImage(source, 0, 0, source.Width, source.Height);
            }

            int width = bitmap.Width;
            int height = bitmap.Height;
            var background = AverageCornerColor(bitmap);
            var removed = new bool[width * height];
            var queue = new Queue<int>();

            for (int x = 0; x < width; x++)
            {
                TryQueue(bitmap, x, 0, background, removed, queue);
                TryQueue(bitmap, x, height - 1, background, removed, queue);
            }

            for (int y = 1; y < height - 1; y++)
            {
                TryQueue(bitmap, 0, y, background, removed, queue);
                TryQueue(bitmap, width - 1, y, background, removed, queue);
            }

            while (queue.Count > 0)
            {
                int index = queue.Dequeue();
                int x = index % width;
                int y = index / width;

                TryQueue(bitmap, x - 1, y, background, removed, queue);
                TryQueue(bitmap, x + 1, y, background, removed, queue);
                TryQueue(bitmap, x, y - 1, background, removed, queue);
                TryQueue(bitmap, x, y + 1, background, removed, queue);
            }

            for (int y = 0; y < height; y++)
            {
                for (int x = 0; x < width; x++)
                {
                    int index = (y * width) + x;
                    var pixel = bitmap.GetPixel(x, y);

                    if (removed[index])
                    {
                        bitmap.SetPixel(x, y, Color.FromArgb(0, pixel.R, pixel.G, pixel.B));
                        continue;
                    }

                    if (!HasRemovedNeighbor(removed, width, height, x, y))
                    {
                        continue;
                    }

                    double distance = ColorDistance(pixel, background);
                    if (distance >= 190)
                    {
                        continue;
                    }

                    double alphaFactor = Clamp((distance - 28.0) / 128.0, 0.0, 1.0);
                    int alpha = (int)Math.Round(pixel.A * alphaFactor);
                    bitmap.SetPixel(x, y, Color.FromArgb(alpha, pixel.R, pixel.G, pixel.B));
                }
            }

            bitmap.Save(outputPath, ImageFormat.Png);
        }
    }

    private static void TryQueue(Bitmap bitmap, int x, int y, Color background, bool[] removed, Queue<int> queue)
    {
        if (x < 0 || y < 0 || x >= bitmap.Width || y >= bitmap.Height)
        {
            return;
        }

        int index = (y * bitmap.Width) + x;
        if (removed[index])
        {
            return;
        }

        var pixel = bitmap.GetPixel(x, y);
        if (!IsBackgroundLike(pixel, background))
        {
            return;
        }

        removed[index] = true;
        queue.Enqueue(index);
    }

    private static bool IsBackgroundLike(Color pixel, Color background)
    {
        if (pixel.A < 10)
        {
            return true;
        }

        double distance = ColorDistance(pixel, background);
        int blueBias = pixel.B - Math.Max(pixel.R, pixel.G);
        int brightness = Math.Max(pixel.R, Math.Max(pixel.G, pixel.B));

        bool closeToBackground = distance <= 160;
        bool softMatch = distance <= 195 && brightness >= 130;
        bool blueEnough = pixel.B >= pixel.R + 22 && pixel.B >= pixel.G + 14;
        bool notTooDark = brightness >= 105;

        return blueEnough && notTooDark && (closeToBackground || softMatch || (blueBias >= 24 && distance <= 180));
    }

    private static bool HasRemovedNeighbor(bool[] removed, int width, int height, int x, int y)
    {
        for (int ny = Math.Max(0, y - 1); ny <= Math.Min(height - 1, y + 1); ny++)
        {
            for (int nx = Math.Max(0, x - 1); nx <= Math.Min(width - 1, x + 1); nx++)
            {
                if (nx == x && ny == y)
                {
                    continue;
                }

                if (removed[(ny * width) + nx])
                {
                    return true;
                }
            }
        }

        return false;
    }

    private static Color AverageCornerColor(Bitmap bitmap)
    {
        int sample = Math.Max(20, Math.Min(bitmap.Width, bitmap.Height) / 10);
        long r = 0;
        long g = 0;
        long b = 0;
        long count = 0;

        AccumulateCorner(bitmap, 0, 0, sample, ref r, ref g, ref b, ref count);
        AccumulateCorner(bitmap, bitmap.Width - sample, 0, sample, ref r, ref g, ref b, ref count);
        AccumulateCorner(bitmap, 0, bitmap.Height - sample, sample, ref r, ref g, ref b, ref count);
        AccumulateCorner(bitmap, bitmap.Width - sample, bitmap.Height - sample, sample, ref r, ref g, ref b, ref count);

        return Color.FromArgb(
            (int)(r / count),
            (int)(g / count),
            (int)(b / count)
        );
    }

    private static void AccumulateCorner(Bitmap bitmap, int startX, int startY, int sample, ref long r, ref long g, ref long b, ref long count)
    {
        for (int y = startY; y < startY + sample; y++)
        {
            for (int x = startX; x < startX + sample; x++)
            {
                var pixel = bitmap.GetPixel(x, y);
                r += pixel.R;
                g += pixel.G;
                b += pixel.B;
                count++;
            }
        }
    }

    private static double ColorDistance(Color a, Color b)
    {
        int dr = a.R - b.R;
        int dg = a.G - b.G;
        int db = a.B - b.B;

        return Math.Sqrt((dr * dr) + (dg * dg) + (db * db));
    }

    private static double Clamp(double value, double min, double max)
    {
        if (value < min)
        {
            return min;
        }

        if (value > max)
        {
            return max;
        }

        return value;
    }
}
"@

Add-Type -TypeDefinition $code -ReferencedAssemblies System.Drawing
[BackgroundRemoval]::Process($sourcePath, $outputPath)
Write-Output $outputPath


