<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteContentReport extends \Google\Model
{
  
  public $reportCreateTimestamp;
  protected $reportJustificationType = AppsDynamiteContentReportJustification::class;
  protected $reportJustificationDataType = '';
  protected $reportTypeType = AppsDynamiteSharedContentReportType::class;
  protected $reportTypeDataType = '';
  protected $reporterUserIdType = AppsDynamiteUserId::class;
  protected $reporterUserIdDataType = '';
  
  public $revisionCreateTimestamp;

  
  public function setReportCreateTimestamp($reportCreateTimestamp)
  {
    $this->reportCreateTimestamp = $reportCreateTimestamp;
  }
  
  public function getReportCreateTimestamp()
  {
    return $this->reportCreateTimestamp;
  }
  
  public function setReportJustification(AppsDynamiteContentReportJustification $reportJustification)
  {
    $this->reportJustification = $reportJustification;
  }
  
  public function getReportJustification()
  {
    return $this->reportJustification;
  }
  
  public function setReportType(AppsDynamiteSharedContentReportType $reportType)
  {
    $this->reportType = $reportType;
  }
  
  public function getReportType()
  {
    return $this->reportType;
  }
  
  public function setReporterUserId(AppsDynamiteUserId $reporterUserId)
  {
    $this->reporterUserId = $reporterUserId;
  }
  
  public function getReporterUserId()
  {
    return $this->reporterUserId;
  }
  
  public function setRevisionCreateTimestamp($revisionCreateTimestamp)
  {
    $this->revisionCreateTimestamp = $revisionCreateTimestamp;
  }
  
  public function getRevisionCreateTimestamp()
  {
    return $this->revisionCreateTimestamp;
  }
}


class_alias(AppsDynamiteContentReport::class, 'Google_Service_CloudSearch_AppsDynamiteContentReport');
