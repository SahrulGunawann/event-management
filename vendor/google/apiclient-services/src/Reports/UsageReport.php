<?php


namespace Google\Service\Reports;

class UsageReport extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $date;
  protected $entityType = UsageReportEntity::class;
  protected $entityDataType = '';
  
  public $etag;
  
  public $kind;
  protected $parametersType = UsageReportParameters::class;
  protected $parametersDataType = 'array';

  
  public function setDate($date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setEntity(UsageReportEntity $entity)
  {
    $this->entity = $entity;
  }
  
  public function getEntity()
  {
    return $this->entity;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(UsageReport::class, 'Google_Service_Reports_UsageReport');
