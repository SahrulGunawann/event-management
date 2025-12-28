<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1ResolvedPolicy extends \Google\Model
{
  protected $addedSourceKeyType = GoogleChromePolicyV1PolicyTargetKey::class;
  protected $addedSourceKeyDataType = '';
  protected $sourceKeyType = GoogleChromePolicyV1PolicyTargetKey::class;
  protected $sourceKeyDataType = '';
  protected $targetKeyType = GoogleChromePolicyV1PolicyTargetKey::class;
  protected $targetKeyDataType = '';
  protected $valueType = GoogleChromePolicyV1PolicyValue::class;
  protected $valueDataType = '';

  
  public function setAddedSourceKey(GoogleChromePolicyV1PolicyTargetKey $addedSourceKey)
  {
    $this->addedSourceKey = $addedSourceKey;
  }
  
  public function getAddedSourceKey()
  {
    return $this->addedSourceKey;
  }
  
  public function setSourceKey(GoogleChromePolicyV1PolicyTargetKey $sourceKey)
  {
    $this->sourceKey = $sourceKey;
  }
  
  public function getSourceKey()
  {
    return $this->sourceKey;
  }
  
  public function setTargetKey(GoogleChromePolicyV1PolicyTargetKey $targetKey)
  {
    $this->targetKey = $targetKey;
  }
  
  public function getTargetKey()
  {
    return $this->targetKey;
  }
  
  public function setValue(GoogleChromePolicyV1PolicyValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleChromePolicyV1ResolvedPolicy::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1ResolvedPolicy');
