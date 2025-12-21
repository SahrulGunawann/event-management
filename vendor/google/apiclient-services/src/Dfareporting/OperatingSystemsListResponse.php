<?php


namespace Google\Service\Dfareporting;

class OperatingSystemsListResponse extends \Google\Collection
{
  protected $collection_key = 'operatingSystems';
  
  public $kind;
  protected $operatingSystemsType = OperatingSystem::class;
  protected $operatingSystemsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOperatingSystems($operatingSystems)
  {
    $this->operatingSystems = $operatingSystems;
  }
  
  public function getOperatingSystems()
  {
    return $this->operatingSystems;
  }
}


class_alias(OperatingSystemsListResponse::class, 'Google_Service_Dfareporting_OperatingSystemsListResponse');
