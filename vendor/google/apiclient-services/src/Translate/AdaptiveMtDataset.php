<?php


namespace Google\Service\Translate;

class AdaptiveMtDataset extends \Google\Model
{
  
  public $createTime;
  
  public $displayName;
  
  public $exampleCount;
  
  public $name;
  
  public $sourceLanguageCode;
  
  public $targetLanguageCode;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExampleCount($exampleCount)
  {
    $this->exampleCount = $exampleCount;
  }
  
  public function getExampleCount()
  {
    return $this->exampleCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceLanguageCode($sourceLanguageCode)
  {
    $this->sourceLanguageCode = $sourceLanguageCode;
  }
  
  public function getSourceLanguageCode()
  {
    return $this->sourceLanguageCode;
  }
  
  public function setTargetLanguageCode($targetLanguageCode)
  {
    $this->targetLanguageCode = $targetLanguageCode;
  }
  
  public function getTargetLanguageCode()
  {
    return $this->targetLanguageCode;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(AdaptiveMtDataset::class, 'Google_Service_Translate_AdaptiveMtDataset');
