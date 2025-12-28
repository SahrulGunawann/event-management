<?php


namespace Google\Service\Datastream;

class StreamObject extends \Google\Collection
{
  protected $collection_key = 'errors';
  protected $backfillJobType = BackfillJob::class;
  protected $backfillJobDataType = '';
  
  public $createTime;
  protected $customizationRulesType = CustomizationRule::class;
  protected $customizationRulesDataType = 'array';
  
  public $displayName;
  protected $errorsType = Error::class;
  protected $errorsDataType = 'array';
  
  public $name;
  protected $sourceObjectType = SourceObjectIdentifier::class;
  protected $sourceObjectDataType = '';
  
  public $updateTime;

  
  public function setBackfillJob(BackfillJob $backfillJob)
  {
    $this->backfillJob = $backfillJob;
  }
  
  public function getBackfillJob()
  {
    return $this->backfillJob;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomizationRules($customizationRules)
  {
    $this->customizationRules = $customizationRules;
  }
  
  public function getCustomizationRules()
  {
    return $this->customizationRules;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceObject(SourceObjectIdentifier $sourceObject)
  {
    $this->sourceObject = $sourceObject;
  }
  
  public function getSourceObject()
  {
    return $this->sourceObject;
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


class_alias(StreamObject::class, 'Google_Service_Datastream_StreamObject');
