<?php


namespace Google\Service\Spanner;

class KeyRangeInfos extends \Google\Collection
{
  protected $collection_key = 'infos';
  protected $infosType = KeyRangeInfo::class;
  protected $infosDataType = 'array';
  
  public $totalSize;

  
  public function setInfos($infos)
  {
    $this->infos = $infos;
  }
  
  public function getInfos()
  {
    return $this->infos;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(KeyRangeInfos::class, 'Google_Service_Spanner_KeyRangeInfos');
