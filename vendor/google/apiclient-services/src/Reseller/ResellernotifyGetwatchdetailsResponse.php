<?php


namespace Google\Service\Reseller;

class ResellernotifyGetwatchdetailsResponse extends \Google\Collection
{
  protected $collection_key = 'serviceAccountEmailAddresses';
  
  public $serviceAccountEmailAddresses;
  
  public $topicName;

  
  public function setServiceAccountEmailAddresses($serviceAccountEmailAddresses)
  {
    $this->serviceAccountEmailAddresses = $serviceAccountEmailAddresses;
  }
  
  public function getServiceAccountEmailAddresses()
  {
    return $this->serviceAccountEmailAddresses;
  }
  
  public function setTopicName($topicName)
  {
    $this->topicName = $topicName;
  }
  
  public function getTopicName()
  {
    return $this->topicName;
  }
}


class_alias(ResellernotifyGetwatchdetailsResponse::class, 'Google_Service_Reseller_ResellernotifyGetwatchdetailsResponse');
