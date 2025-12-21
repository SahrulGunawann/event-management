<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2DeltaUpdateLabelResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = GoogleAppsDriveLabelsV2DeltaUpdateLabelResponseResponse::class;
  protected $responsesDataType = 'array';
  protected $updatedLabelType = GoogleAppsDriveLabelsV2Label::class;
  protected $updatedLabelDataType = '';

  
  public function setResponses($responses)
  {
    $this->responses = $responses;
  }
  
  public function getResponses()
  {
    return $this->responses;
  }
  
  public function setUpdatedLabel(GoogleAppsDriveLabelsV2Label $updatedLabel)
  {
    $this->updatedLabel = $updatedLabel;
  }
  
  public function getUpdatedLabel()
  {
    return $this->updatedLabel;
  }
}


class_alias(GoogleAppsDriveLabelsV2DeltaUpdateLabelResponse::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2DeltaUpdateLabelResponse');
