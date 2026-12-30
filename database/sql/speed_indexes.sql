-- BAC speed indexes. Shudhu index add hoy, kono data/column bodlay na.
-- Age database backup nin. Barbar chalale-o problem nei (IF NOT EXISTS, MariaDB).

ALTER TABLE `finance_transactions`
  ADD INDEX IF NOT EXISTS `idx_ft_acid` (`acid`,`status`,`voucher_date`,`balance_type`,`amount`),
  ADD INDEX IF NOT EXISTS `idx_ft_invoice` (`invoice_no`,`acid`),
  ADD INDEX IF NOT EXISTS `idx_ft_voucher_no` (`voucher_no`),
  ADD INDEX IF NOT EXISTS `idx_ft_voucher_date` (`voucher_date`);

ALTER TABLE `stocks`
  ADD INDEX IF NOT EXISTS `idx_st_invoice` (`invoice_no`),
  ADD INDEX IF NOT EXISTS `idx_st_date` (`stock_date`),
  ADD INDEX IF NOT EXISTS `idx_st_prod_wh_date` (`product_id`,`warehouse_id`,`stock_date`),
  ADD INDEX IF NOT EXISTS `idx_st_challan` (`delivery_challan_no`);

ALTER TABLE `customers`
  ADD INDEX IF NOT EXISTS `idx_cust_ac` (`ac_id`),
  ADD INDEX IF NOT EXISTS `idx_cust_type` (`customer_type`,`status`);

ALTER TABLE `suppliers` ADD INDEX IF NOT EXISTS `idx_sup_ac` (`ac_id`);

ALTER TABLE `finance_accounts`
  ADD INDEX IF NOT EXISTS `idx_fa_group` (`account_group_code`,`account_status`),
  ADD INDEX IF NOT EXISTS `idx_fa_fgid` (`financegroup_id`);

ALTER TABLE `activity_log`
  ADD INDEX IF NOT EXISTS `idx_al_subject` (`subject_type`,`subject_id`);

ANALYZE TABLE `finance_transactions`, `stocks`, `customers`, `suppliers`, `finance_accounts`;
