<?php


namespace Google\Service\ChecksService;

class AnalyzePrivacyPolicyResponse extends \Google\Collection
{
  protected $collection_key = 'sectionAnnotations';
  protected $dataPurposeAnnotationsType = PolicyPurposeOfUseAnnotation::class;
  protected $dataPurposeAnnotationsDataType = 'array';
  protected $dataTypeAnnotationsType = PolicyDataTypeAnnotation::class;
  protected $dataTypeAnnotationsDataType = 'array';
  
  public $htmlContent;
  protected $lastUpdatedDateInfoType = LastUpdatedDate::class;
  protected $lastUpdatedDateInfoDataType = '';
  protected $sectionAnnotationsType = PolicySectionAnnotation::class;
  protected $sectionAnnotationsDataType = 'array';

  
  public function setDataPurposeAnnotations($dataPurposeAnnotations)
  {
    $this->dataPurposeAnnotations = $dataPurposeAnnotations;
  }
  
  public function getDataPurposeAnnotations()
  {
    return $this->dataPurposeAnnotations;
  }
  
  public function setDataTypeAnnotations($dataTypeAnnotations)
  {
    $this->dataTypeAnnotations = $dataTypeAnnotations;
  }
  
  public function getDataTypeAnnotations()
  {
    return $this->dataTypeAnnotations;
  }
  
  public function setHtmlContent($htmlContent)
  {
    $this->htmlContent = $htmlContent;
  }
  
  public function getHtmlContent()
  {
    return $this->htmlContent;
  }
  
  public function setLastUpdatedDateInfo(LastUpdatedDate $lastUpdatedDateInfo)
  {
    $this->lastUpdatedDateInfo = $lastUpdatedDateInfo;
  }
  
  public function getLastUpdatedDateInfo()
  {
    return $this->lastUpdatedDateInfo;
  }
  
  public function setSectionAnnotations($sectionAnnotations)
  {
    $this->sectionAnnotations = $sectionAnnotations;
  }
  
  public function getSectionAnnotations()
  {
    return $this->sectionAnnotations;
  }
}


class_alias(AnalyzePrivacyPolicyResponse::class, 'Google_Service_ChecksService_AnalyzePrivacyPolicyResponse');
