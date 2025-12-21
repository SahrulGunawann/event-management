<?php


namespace Google\Service\AdMob;

class GenerateMediationReportResponse extends \Google\Model
{
  protected $footerType = ReportFooter::class;
  protected $footerDataType = '';
  protected $headerType = ReportHeader::class;
  protected $headerDataType = '';
  protected $rowType = ReportRow::class;
  protected $rowDataType = '';

  
  public function setFooter(ReportFooter $footer)
  {
    $this->footer = $footer;
  }
  
  public function getFooter()
  {
    return $this->footer;
  }
  
  public function setHeader(ReportHeader $header)
  {
    $this->header = $header;
  }
  
  public function getHeader()
  {
    return $this->header;
  }
  
  public function setRow(ReportRow $row)
  {
    $this->row = $row;
  }
  
  public function getRow()
  {
    return $this->row;
  }
}


class_alias(GenerateMediationReportResponse::class, 'Google_Service_AdMob_GenerateMediationReportResponse');
