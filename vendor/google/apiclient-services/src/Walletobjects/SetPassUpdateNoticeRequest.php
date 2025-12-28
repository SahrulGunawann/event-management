<?php


namespace Google\Service\Walletobjects;

class SetPassUpdateNoticeRequest extends \Google\Model
{
  
  public $externalPassId;
  
  public $updateUri;
  
  public $updatedPassJwtSignature;

  
  public function setExternalPassId($externalPassId)
  {
    $this->externalPassId = $externalPassId;
  }
  
  public function getExternalPassId()
  {
    return $this->externalPassId;
  }
  
  public function setUpdateUri($updateUri)
  {
    $this->updateUri = $updateUri;
  }
  
  public function getUpdateUri()
  {
    return $this->updateUri;
  }
  
  public function setUpdatedPassJwtSignature($updatedPassJwtSignature)
  {
    $this->updatedPassJwtSignature = $updatedPassJwtSignature;
  }
  
  public function getUpdatedPassJwtSignature()
  {
    return $this->updatedPassJwtSignature;
  }
}


class_alias(SetPassUpdateNoticeRequest::class, 'Google_Service_Walletobjects_SetPassUpdateNoticeRequest');
