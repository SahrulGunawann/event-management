<?php


namespace Google\Service\DataTransfer;

class Application extends \Google\Collection
{
  protected $collection_key = 'transferParams';
  
  public $etag;
  
  public $id;
  
  public $kind;
  
  public $name;
  protected $transferParamsType = ApplicationTransferParam::class;
  protected $transferParamsDataType = 'array';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTransferParams($transferParams)
  {
    $this->transferParams = $transferParams;
  }
  
  public function getTransferParams()
  {
    return $this->transferParams;
  }
}


class_alias(Application::class, 'Google_Service_DataTransfer_Application');
