<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ImportProductsRequest extends \Google\Model
{
  
  public const RECONCILIATION_MODE_RECONCILIATION_MODE_UNSPECIFIED = 'RECONCILIATION_MODE_UNSPECIFIED';
  
  public const RECONCILIATION_MODE_INCREMENTAL = 'INCREMENTAL';
  
  public const RECONCILIATION_MODE_FULL = 'FULL';
  protected $errorsConfigType = GoogleCloudRetailV2ImportErrorsConfig::class;
  protected $errorsConfigDataType = '';
  protected $inputConfigType = GoogleCloudRetailV2ProductInputConfig::class;
  protected $inputConfigDataType = '';
  
  public $notificationPubsubTopic;
  
  public $reconciliationMode;
  
  public $requestId;
  
  public $updateMask;

  
  public function setErrorsConfig(GoogleCloudRetailV2ImportErrorsConfig $errorsConfig)
  {
    $this->errorsConfig = $errorsConfig;
  }
  
  public function getErrorsConfig()
  {
    return $this->errorsConfig;
  }
  
  public function setInputConfig(GoogleCloudRetailV2ProductInputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
  
  public function setNotificationPubsubTopic($notificationPubsubTopic)
  {
    $this->notificationPubsubTopic = $notificationPubsubTopic;
  }
  
  public function getNotificationPubsubTopic()
  {
    return $this->notificationPubsubTopic;
  }
  
  public function setReconciliationMode($reconciliationMode)
  {
    $this->reconciliationMode = $reconciliationMode;
  }
  
  public function getReconciliationMode()
  {
    return $this->reconciliationMode;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudRetailV2ImportProductsRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ImportProductsRequest');
