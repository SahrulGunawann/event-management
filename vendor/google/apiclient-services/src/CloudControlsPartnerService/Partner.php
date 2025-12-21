<?php


namespace Google\Service\CloudControlsPartnerService;

class Partner extends \Google\Collection
{
  protected $collection_key = 'skus';
  
  public $createTime;
  protected $ekmSolutionsType = EkmMetadata::class;
  protected $ekmSolutionsDataType = 'array';
  
  public $name;
  
  public $operatedCloudRegions;
  
  public $partnerProjectId;
  protected $skusType = Sku::class;
  protected $skusDataType = 'array';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEkmSolutions($ekmSolutions)
  {
    $this->ekmSolutions = $ekmSolutions;
  }
  
  public function getEkmSolutions()
  {
    return $this->ekmSolutions;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperatedCloudRegions($operatedCloudRegions)
  {
    $this->operatedCloudRegions = $operatedCloudRegions;
  }
  
  public function getOperatedCloudRegions()
  {
    return $this->operatedCloudRegions;
  }
  
  public function setPartnerProjectId($partnerProjectId)
  {
    $this->partnerProjectId = $partnerProjectId;
  }
  
  public function getPartnerProjectId()
  {
    return $this->partnerProjectId;
  }
  
  public function setSkus($skus)
  {
    $this->skus = $skus;
  }
  
  public function getSkus()
  {
    return $this->skus;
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


class_alias(Partner::class, 'Google_Service_CloudControlsPartnerService_Partner');
