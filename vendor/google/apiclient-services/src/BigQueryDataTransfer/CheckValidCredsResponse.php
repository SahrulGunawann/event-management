<?php


namespace Google\Service\BigQueryDataTransfer;

class CheckValidCredsResponse extends \Google\Model
{
  
  public $hasValidCreds;

  
  public function setHasValidCreds($hasValidCreds)
  {
    $this->hasValidCreds = $hasValidCreds;
  }
  
  public function getHasValidCreds()
  {
    return $this->hasValidCreds;
  }
}


class_alias(CheckValidCredsResponse::class, 'Google_Service_BigQueryDataTransfer_CheckValidCredsResponse');
