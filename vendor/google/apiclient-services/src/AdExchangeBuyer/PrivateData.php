<?php


namespace Google\Service\AdExchangeBuyer;

class PrivateData extends \Google\Model
{
  public $referenceId;
  public $referencePayload;

  public function setReferenceId($referenceId)
  {
    $this->referenceId = $referenceId;
  }
  public function getReferenceId()
  {
    return $this->referenceId;
  }
  public function setReferencePayload($referencePayload)
  {
    $this->referencePayload = $referencePayload;
  }
  public function getReferencePayload()
  {
    return $this->referencePayload;
  }
}


class_alias(PrivateData::class, 'Google_Service_AdExchangeBuyer_PrivateData');
