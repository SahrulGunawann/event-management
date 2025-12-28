<?php


namespace Google\Service\ParameterManager;

class Parameter extends \Google\Model
{
  
  public const FORMAT_PARAMETER_FORMAT_UNSPECIFIED = 'PARAMETER_FORMAT_UNSPECIFIED';
  
  public const FORMAT_UNFORMATTED = 'UNFORMATTED';
  
  public const FORMAT_YAML = 'YAML';
  
  public const FORMAT_JSON = 'JSON';
  
  public $createTime;
  
  public $format;
  
  public $kmsKey;
  
  public $labels;
  
  public $name;
  protected $policyMemberType = ResourcePolicyMember::class;
  protected $policyMemberDataType = '';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPolicyMember(ResourcePolicyMember $policyMember)
  {
    $this->policyMember = $policyMember;
  }
  
  public function getPolicyMember()
  {
    return $this->policyMember;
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


class_alias(Parameter::class, 'Google_Service_ParameterManager_Parameter');
