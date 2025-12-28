<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DeidentifyConfig extends \Google\Model
{
  protected $imageTransformationsType = GooglePrivacyDlpV2ImageTransformations::class;
  protected $imageTransformationsDataType = '';
  protected $infoTypeTransformationsType = GooglePrivacyDlpV2InfoTypeTransformations::class;
  protected $infoTypeTransformationsDataType = '';
  protected $recordTransformationsType = GooglePrivacyDlpV2RecordTransformations::class;
  protected $recordTransformationsDataType = '';
  protected $transformationErrorHandlingType = GooglePrivacyDlpV2TransformationErrorHandling::class;
  protected $transformationErrorHandlingDataType = '';

  
  public function setImageTransformations(GooglePrivacyDlpV2ImageTransformations $imageTransformations)
  {
    $this->imageTransformations = $imageTransformations;
  }
  
  public function getImageTransformations()
  {
    return $this->imageTransformations;
  }
  
  public function setInfoTypeTransformations(GooglePrivacyDlpV2InfoTypeTransformations $infoTypeTransformations)
  {
    $this->infoTypeTransformations = $infoTypeTransformations;
  }
  
  public function getInfoTypeTransformations()
  {
    return $this->infoTypeTransformations;
  }
  
  public function setRecordTransformations(GooglePrivacyDlpV2RecordTransformations $recordTransformations)
  {
    $this->recordTransformations = $recordTransformations;
  }
  
  public function getRecordTransformations()
  {
    return $this->recordTransformations;
  }
  
  public function setTransformationErrorHandling(GooglePrivacyDlpV2TransformationErrorHandling $transformationErrorHandling)
  {
    $this->transformationErrorHandling = $transformationErrorHandling;
  }
  
  public function getTransformationErrorHandling()
  {
    return $this->transformationErrorHandling;
  }
}


class_alias(GooglePrivacyDlpV2DeidentifyConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2DeidentifyConfig');
