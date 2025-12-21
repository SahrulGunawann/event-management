<?php


namespace Google\Service\CertificateManager;

class CertificateMap extends \Google\Collection
{
  protected $collection_key = 'gclbTargets';
  
  public $createTime;
  
  public $description;
  protected $gclbTargetsType = GclbTarget::class;
  protected $gclbTargetsDataType = 'array';
  
  public $labels;
  
  public $name;
  
  public $updateTime;

  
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
  
  public function setGclbTargets($gclbTargets)
  {
    $this->gclbTargets = $gclbTargets;
  }
  
  public function getGclbTargets()
  {
    return $this->gclbTargets;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(CertificateMap::class, 'Google_Service_CertificateManager_CertificateMap');
