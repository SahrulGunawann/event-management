<?php


namespace Google\Service\Dfareporting;

class OperatingSystemVersionsListResponse extends \Google\Collection
{
  protected $collection_key = 'operatingSystemVersions';
  
  public $kind;
  protected $operatingSystemVersionsType = OperatingSystemVersion::class;
  protected $operatingSystemVersionsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOperatingSystemVersions($operatingSystemVersions)
  {
    $this->operatingSystemVersions = $operatingSystemVersions;
  }
  
  public function getOperatingSystemVersions()
  {
    return $this->operatingSystemVersions;
  }
}


class_alias(OperatingSystemVersionsListResponse::class, 'Google_Service_Dfareporting_OperatingSystemVersionsListResponse');
