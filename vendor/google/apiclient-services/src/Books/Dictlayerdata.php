<?php


namespace Google\Service\Books;

class Dictlayerdata extends \Google\Model
{
  protected $commonType = DictlayerdataCommon::class;
  protected $commonDataType = '';
  protected $dictType = DictlayerdataDict::class;
  protected $dictDataType = '';
  
  public $kind;

  
  public function setCommon(DictlayerdataCommon $common)
  {
    $this->common = $common;
  }
  
  public function getCommon()
  {
    return $this->common;
  }
  
  public function setDict(DictlayerdataDict $dict)
  {
    $this->dict = $dict;
  }
  
  public function getDict()
  {
    return $this->dict;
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


class_alias(Dictlayerdata::class, 'Google_Service_Books_Dictlayerdata');
