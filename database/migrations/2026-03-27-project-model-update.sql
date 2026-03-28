USE developer_portfolio;

ALTER TABLE projects
    ADD COLUMN project_type VARCHAR(100) NULL AFTER slug,
    ADD COLUMN technologies_used TEXT NULL AFTER description;

UPDATE projects
SET project_type = COALESCE(NULLIF(category, ''), NULLIF(label, ''), 'Website')
WHERE project_type IS NULL OR project_type = '';

ALTER TABLE projects
    MODIFY COLUMN project_type VARCHAR(100) NOT NULL;
