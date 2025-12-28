<?php


namespace Google\Service\SecurityPosture;

class Report extends \Google\Model
{
  
  public $createTime;
  protected $iacValidationReportType = IaCValidationReport::class;
  protected $iacValidationReportDataType = '';
  
  public $name;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setIacValidationReport(IaCValidationReport $iacValidationReport)
  {
    $this->iacValidationReport = $iacValidationReport;
  }
  
  public function getIacValidationReport()
  {
    return $this->iacValidationReport;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Report::class, 'Google_Service_SecurityPosture_Report');
