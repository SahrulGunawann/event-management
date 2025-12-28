<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaCheckDataSecurityEvidence extends \Google\Collection
{
  protected $collection_key = 'dataInTransitInfo';
  protected $dataInTransitInfoType = GoogleChecksReportV1alphaCheckDataSecurityEvidenceDataInTransitInfo::class;
  protected $dataInTransitInfoDataType = 'array';

  
  public function setDataInTransitInfo($dataInTransitInfo)
  {
    $this->dataInTransitInfo = $dataInTransitInfo;
  }
  
  public function getDataInTransitInfo()
  {
    return $this->dataInTransitInfo;
  }
}


class_alias(GoogleChecksReportV1alphaCheckDataSecurityEvidence::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaCheckDataSecurityEvidence');
