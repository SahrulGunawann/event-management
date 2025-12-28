<?php


namespace Google\Service\Spanner;

class IndexedKeyRangeInfos extends \Google\Model
{
  protected $keyRangeInfosType = KeyRangeInfos::class;
  protected $keyRangeInfosDataType = 'map';

  
  public function setKeyRangeInfos($keyRangeInfos)
  {
    $this->keyRangeInfos = $keyRangeInfos;
  }
  
  public function getKeyRangeInfos()
  {
    return $this->keyRangeInfos;
  }
}


class_alias(IndexedKeyRangeInfos::class, 'Google_Service_Spanner_IndexedKeyRangeInfos');
