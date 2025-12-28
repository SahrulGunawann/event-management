<?php


namespace Google\Service\ShoppingContent;

class Datafeed extends \Google\Collection
{
  protected $collection_key = 'targets';
  
  public $attributeLanguage;
  
  public $contentType;
  protected $fetchScheduleType = DatafeedFetchSchedule::class;
  protected $fetchScheduleDataType = '';
  
  public $fileName;
  protected $formatType = DatafeedFormat::class;
  protected $formatDataType = '';
  
  public $id;
  
  public $kind;
  
  public $name;
  protected $targetsType = DatafeedTarget::class;
  protected $targetsDataType = 'array';

  
  public function setAttributeLanguage($attributeLanguage)
  {
    $this->attributeLanguage = $attributeLanguage;
  }
  
  public function getAttributeLanguage()
  {
    return $this->attributeLanguage;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setFetchSchedule(DatafeedFetchSchedule $fetchSchedule)
  {
    $this->fetchSchedule = $fetchSchedule;
  }
  
  public function getFetchSchedule()
  {
    return $this->fetchSchedule;
  }
  
  public function setFileName($fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
  
  public function setFormat(DatafeedFormat $format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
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
  
  public function setTargets($targets)
  {
    $this->targets = $targets;
  }
  
  public function getTargets()
  {
    return $this->targets;
  }
}


class_alias(Datafeed::class, 'Google_Service_ShoppingContent_Datafeed');
