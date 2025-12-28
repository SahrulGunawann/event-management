<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1SpecMetadata extends \Google\Model
{
  
  public $originalCreateTime;
  
  public $originalId;
  
  public $originalUpdateTime;
  protected $specType = GoogleCloudApihubV1Spec::class;
  protected $specDataType = '';

  
  public function setOriginalCreateTime($originalCreateTime)
  {
    $this->originalCreateTime = $originalCreateTime;
  }
  
  public function getOriginalCreateTime()
  {
    return $this->originalCreateTime;
  }
  
  public function setOriginalId($originalId)
  {
    $this->originalId = $originalId;
  }
  
  public function getOriginalId()
  {
    return $this->originalId;
  }
  
  public function setOriginalUpdateTime($originalUpdateTime)
  {
    $this->originalUpdateTime = $originalUpdateTime;
  }
  
  public function getOriginalUpdateTime()
  {
    return $this->originalUpdateTime;
  }
  
  public function setSpec(GoogleCloudApihubV1Spec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(GoogleCloudApihubV1SpecMetadata::class, 'Google_Service_APIhub_GoogleCloudApihubV1SpecMetadata');
