<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\Approval;
use Google\Service\Drive\ApprovalList;


class Approvals extends \Google\Service\Resource
{
  
  public function get($fileId, $approvalId, $optParams = [])
  {
    $params = ['fileId' => $fileId, 'approvalId' => $approvalId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Approval::class);
  }
  
  public function listApprovals($fileId, $optParams = [])
  {
    $params = ['fileId' => $fileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ApprovalList::class);
  }
}


class_alias(Approvals::class, 'Google_Service_Drive_Resource_Approvals');
