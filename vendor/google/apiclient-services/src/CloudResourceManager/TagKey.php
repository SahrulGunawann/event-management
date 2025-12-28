<?php


namespace Google\Service\CloudResourceManager;

class TagKey extends \Google\Model
{
  
  public const PURPOSE_PURPOSE_UNSPECIFIED = 'PURPOSE_UNSPECIFIED';
  
  public const PURPOSE_GCE_FIREWALL = 'GCE_FIREWALL';
  
  public const PURPOSE_DATA_GOVERNANCE = 'DATA_GOVERNANCE';
  
  public $allowedValuesRegex;
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $name;
  
  public $namespacedName;
  
  public $parent;
  
  public $purpose;
  
  public $purposeData;
  
  public $shortName;
  
  public $updateTime;

  
  public function setAllowedValuesRegex($allowedValuesRegex)
  {
    $this->allowedValuesRegex = $allowedValuesRegex;
  }
  
  public function getAllowedValuesRegex()
  {
    return $this->allowedValuesRegex;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNamespacedName($namespacedName)
  {
    $this->namespacedName = $namespacedName;
  }
  
  public function getNamespacedName()
  {
    return $this->namespacedName;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPurpose($purpose)
  {
    $this->purpose = $purpose;
  }
  
  public function getPurpose()
  {
    return $this->purpose;
  }
  
  public function setPurposeData($purposeData)
  {
    $this->purposeData = $purposeData;
  }
  
  public function getPurposeData()
  {
    return $this->purposeData;
  }
  
  public function setShortName($shortName)
  {
    $this->shortName = $shortName;
  }
  
  public function getShortName()
  {
    return $this->shortName;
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


class_alias(TagKey::class, 'Google_Service_CloudResourceManager_TagKey');
