<?php


namespace Google\Service\Books;

class RequestAccessData extends \Google\Model
{
  protected $concurrentAccessType = ConcurrentAccessRestriction::class;
  protected $concurrentAccessDataType = '';
  protected $downloadAccessType = DownloadAccessRestriction::class;
  protected $downloadAccessDataType = '';
  
  public $kind;

  
  public function setConcurrentAccess(ConcurrentAccessRestriction $concurrentAccess)
  {
    $this->concurrentAccess = $concurrentAccess;
  }
  
  public function getConcurrentAccess()
  {
    return $this->concurrentAccess;
  }
  
  public function setDownloadAccess(DownloadAccessRestriction $downloadAccess)
  {
    $this->downloadAccess = $downloadAccess;
  }
  
  public function getDownloadAccess()
  {
    return $this->downloadAccess;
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


class_alias(RequestAccessData::class, 'Google_Service_Books_RequestAccessData');
