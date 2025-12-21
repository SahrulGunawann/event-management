<?php


namespace Google\Service\AdExchangeBuyer;

class CreativeCorrections extends \Google\Collection
{
  protected $collection_key = 'details';
  protected $contextsType = CreativeCorrectionsContexts::class;
  protected $contextsDataType = 'array';
  public $details;
  public $reason;

  
  public function setContexts($contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
  }
  public function setDetails($details)
  {
    $this->details = $details;
  }
  public function getDetails()
  {
    return $this->details;
  }
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(CreativeCorrections::class, 'Google_Service_AdExchangeBuyer_CreativeCorrections');
