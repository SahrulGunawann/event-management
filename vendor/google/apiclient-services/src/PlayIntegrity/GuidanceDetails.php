<?php


namespace Google\Service\PlayIntegrity;

class GuidanceDetails extends \Google\Collection
{
  protected $collection_key = 'userRemediationDetails';
  protected $userRemediationDetailsType = UserRemediationDetails::class;
  protected $userRemediationDetailsDataType = 'array';

  
  public function setUserRemediationDetails($userRemediationDetails)
  {
    $this->userRemediationDetails = $userRemediationDetails;
  }
  
  public function getUserRemediationDetails()
  {
    return $this->userRemediationDetails;
  }
}


class_alias(GuidanceDetails::class, 'Google_Service_PlayIntegrity_GuidanceDetails');
