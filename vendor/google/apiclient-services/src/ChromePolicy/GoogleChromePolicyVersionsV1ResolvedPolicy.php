<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1ResolvedPolicy extends \Google\Model
{
  protected $addedSourceKeyType = GoogleChromePolicyVersionsV1PolicyTargetKey::class;
  protected $addedSourceKeyDataType = '';
  protected $sourceKeyType = GoogleChromePolicyVersionsV1PolicyTargetKey::class;
  protected $sourceKeyDataType = '';
  protected $targetKeyType = GoogleChromePolicyVersionsV1PolicyTargetKey::class;
  protected $targetKeyDataType = '';
  protected $valueType = GoogleChromePolicyVersionsV1PolicyValue::class;
  protected $valueDataType = '';

  
  public function setAddedSourceKey(GoogleChromePolicyVersionsV1PolicyTargetKey $addedSourceKey)
  {
    $this->addedSourceKey = $addedSourceKey;
  }
  
  public function getAddedSourceKey()
  {
    return $this->addedSourceKey;
  }
  
  public function setSourceKey(GoogleChromePolicyVersionsV1PolicyTargetKey $sourceKey)
  {
    $this->sourceKey = $sourceKey;
  }
  
  public function getSourceKey()
  {
    return $this->sourceKey;
  }
  
  public function setTargetKey(GoogleChromePolicyVersionsV1PolicyTargetKey $targetKey)
  {
    $this->targetKey = $targetKey;
  }
  
  public function getTargetKey()
  {
    return $this->targetKey;
  }
  
  public function setValue(GoogleChromePolicyVersionsV1PolicyValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleChromePolicyVersionsV1ResolvedPolicy::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1ResolvedPolicy');
