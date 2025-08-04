-- Demo users (password for all: demo123)
INSERT INTO users (username, password, department, role) VALUES
('alice', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'HR', 'user'),
('bhavya', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'IT', 'user'),
('charan', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'Finance', 'user'),
('deepa', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'HR', 'user'),
('emma', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'IT', 'user'),
('farhan', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'Finance', 'user'),
('geeta', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'HR', 'user'),
('harsha', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'IT', 'user'),
('isha', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'Finance', 'user'),
('jatin', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'HR', 'user'),
('kavya', '$2y$10$wH6QwQwQwQwQwQwQwQwQwOQwQwQwQwQwQwQwQwQwQwQwQwQwQw', 'IT', 'user');

-- Demo tasks (assign to user IDs 2-12)
INSERT INTO tasks (user_id, title, description, status) VALUES
(2, 'Approve Remote Work Requests', 'Review and respond to WFH submissions.', 'completed'),
(3, 'Prepare Monthly Report', 'Compile and submit the monthly HR report.', 'pending'),
(4, 'Update Website', 'Deploy new features to the company website.', 'in_progress'),
(5, 'Organize Team Meeting', 'Schedule and organize the monthly team meeting.', 'pending'),
(6, 'Payroll Processing', 'Process payroll for all employees.', 'completed'),
(7, 'Recruitment Drive', 'Plan and execute the recruitment drive.', 'in_progress'),
(8, 'Employee Feedback', 'Collect and analyze employee feedback.', 'pending'),
(9, 'Security Audit', 'Conduct IT security audit.', 'completed'),
(10, 'Budget Planning', 'Prepare the annual budget plan.', 'pending'),
(11, 'Training Session', 'Organize a training session for new hires.', 'in_progress'),
(12, 'System Upgrade', 'Upgrade the HR management system.', 'pending'),
(2, 'Client Presentation', 'Prepare presentation for client meeting.', 'completed'),
(3, 'Database Backup', 'Backup all company databases.', 'in_progress'); 