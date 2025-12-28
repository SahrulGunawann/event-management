<?php


namespace Google\Service\AndroidPublisher;

class ExternalOfferInitialAcquisitionDetails extends \Google\Model
{
  
  public $externalTransactionId;

  
  public function setExternalTransactionId($externalTransactionId)
  {
    $this->externalTransactionId = $externalTransactionId;
  }
  
  public function getExternalTransactionId()
  {
    return $this->externalTransactionId;
  }
}


class_alias(ExternalOfferInitialAcquisitionDetails::class, 'Google_Service_AndroidPublisher_ExternalOfferInitialAcquisitionDetails');
