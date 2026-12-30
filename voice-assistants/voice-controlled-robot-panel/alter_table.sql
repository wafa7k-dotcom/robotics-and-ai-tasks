-- شغّليه لو عندك جدول robot_state موجود من قبل بس بدون عمودي source وvoice_text

ALTER TABLE robot_state
    ADD COLUMN source VARCHAR(10) DEFAULT 'button' AFTER command,
    ADD COLUMN voice_text VARCHAR(255) NULL AFTER source;
