<?php


namespace Google\Service\Storage;

class BucketBilling extends \Google\Model
{
  
  public $requesterPays;

  
  public function setRequesterPays($requesterPays)
  {
    $this->requesterPays = $requesterPays;
  }
  
  public function getRequesterPays()
  {
    return $this->requesterPays;
  }
}


class_alias(BucketBilling::class, 'Google_Service_Storage_BucketBilling');
