<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-05-01 00:21:59 --> === AtomMembershipPaymentSearchDetails START ===
ERROR - 2026-05-01 00:21:59 --> Input registerid: 8309211207
ERROR - 2026-05-01 00:21:59 --> Query: SELECT *
FROM `MemberPaymentDetails` as `BaseTbl`
WHERE (`BaseTbl`.`randomid` = '8309211207' 
                  OR `BaseTbl`.`Mobile` = '8309211207')
ORDER BY `id` DESC
ERROR - 2026-05-01 00:21:59 --> Result Count: 0
ERROR - 2026-05-01 00:21:59 --> === END ===
ERROR - 2026-05-01 00:22:24 --> === Atompaymentsearchdetails START ===
ERROR - 2026-05-01 00:22:24 --> DB2 connected successfully
ERROR - 2026-05-01 00:22:24 --> Input registerid: 8309211207
ERROR - 2026-05-01 00:22:24 --> Last Query: SELECT *
FROM `payment_details` as `BaseTbl`
WHERE (`BaseTbl`.`register_id` = '8309211207' 
                 OR `BaseTbl`.`Mobile` = '8309211207')
ORDER BY `id` DESC
ERROR - 2026-05-01 00:22:24 --> Result Count: 0
ERROR - 2026-05-01 00:22:24 --> No records found
ERROR - 2026-05-01 00:22:24 --> Loading view Atompaymentsearchpage
ERROR - 2026-05-01 00:22:24 --> === Atompaymentsearchdetails END ===
