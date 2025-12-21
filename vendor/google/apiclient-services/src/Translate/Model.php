<?php


namespace Google\Service\Translate;

class Model extends \Google\Model
{
  
  public $createTime;
  
  public $dataset;
  
  public $displayName;
  
  public $name;
  
  public $sourceLanguageCode;
  
  public $targetLanguageCode;
  
  public $testExampleCount;
  
  public $trainExampleCount;
  
  public $updateTime;
  
  public $validateExampleCount;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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
  
  public function setTestExampleCount($testExampleCount)
  {
    $this->testExampleCount = $testExampleCount;
  }
  
  public function getTestExampleCount()
  {
    return $this->testExampleCount;
  }
  
  public function setTrainExampleCount($trainExampleCount)
  {
    $this->trainExampleCount = $trainExampleCount;
  }
  
  public function getTrainExampleCount()
  {
    return $this->trainExampleCount;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setValidateExampleCount($validateExampleCount)
  {
    $this->validateExampleCount = $validateExampleCount;
  }
  
  public function getValidateExampleCount()
  {
    return $this->validateExampleCount;
  }
}


class_alias(Model::class, 'Google_Service_Translate_Model');
