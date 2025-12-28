<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class PrivateData extends \Google\Model
{
  
  public $referenceId;

  
  public function setReferenceId($referenceId)
  {
    $this->referenceId = $referenceId;
  }
  
  public function getReferenceId()
  {
    return $this->referenceId;
  }
}


class_alias(PrivateData::class, 'Google_Service_AuthorizedBuyersMarketplace_PrivateData');
