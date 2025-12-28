<?php


namespace Google\Service\Books;

class DownloadAccesses extends \Google\Collection
{
  protected $collection_key = 'downloadAccessList';
  protected $downloadAccessListType = DownloadAccessRestriction::class;
  protected $downloadAccessListDataType = 'array';
  
  public $kind;

  
  public function setDownloadAccessList($downloadAccessList)
  {
    $this->downloadAccessList = $downloadAccessList;
  }
  
  public function getDownloadAccessList()
  {
    return $this->downloadAccessList;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(DownloadAccesses::class, 'Google_Service_Books_DownloadAccesses');
