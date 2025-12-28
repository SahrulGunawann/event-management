<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2UpdateGenerativeQuestionConfigRequest extends \Google\Model
{
  protected $generativeQuestionConfigType = GoogleCloudRetailV2GenerativeQuestionConfig::class;
  protected $generativeQuestionConfigDataType = '';
  
  public $updateMask;

  
  public function setGenerativeQuestionConfig(GoogleCloudRetailV2GenerativeQuestionConfig $generativeQuestionConfig)
  {
    $this->generativeQuestionConfig = $generativeQuestionConfig;
  }
  
  public function getGenerativeQuestionConfig()
  {
    return $this->generativeQuestionConfig;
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


class_alias(GoogleCloudRetailV2UpdateGenerativeQuestionConfigRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2UpdateGenerativeQuestionConfigRequest');
