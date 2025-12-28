<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ImportDataRequest extends \Google\Model
{
  protected $inputConfigType = GoogleCloudDatalabelingV1beta1InputConfig::class;
  protected $inputConfigDataType = '';
  
  public $userEmailAddress;

  
  public function setInputConfig(GoogleCloudDatalabelingV1beta1InputConfig $inputConfig)
  {
    $this->inputConfig = $inputConfig;
  }
  
  public function getInputConfig()
  {
    return $this->inputConfig;
  }
  
  public function setUserEmailAddress($userEmailAddress)
  {
    $this->userEmailAddress = $userEmailAddress;
  }
  
  public function getUserEmailAddress()
  {
    return $this->userEmailAddress;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ImportDataRequest::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ImportDataRequest');
