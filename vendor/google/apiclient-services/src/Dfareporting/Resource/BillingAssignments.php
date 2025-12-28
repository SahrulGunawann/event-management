<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\BillingAssignment;
use Google\Service\Dfareporting\BillingAssignmentsListResponse;


class BillingAssignments extends \Google\Service\Resource
{
  
  public function insert($profileId, $billingProfileId, BillingAssignment $postBody, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'billingProfileId' => $billingProfileId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], BillingAssignment::class);
  }
  
  public function listBillingAssignments($profileId, $billingProfileId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'billingProfileId' => $billingProfileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], BillingAssignmentsListResponse::class);
  }
}


class_alias(BillingAssignments::class, 'Google_Service_Dfareporting_Resource_BillingAssignments');
