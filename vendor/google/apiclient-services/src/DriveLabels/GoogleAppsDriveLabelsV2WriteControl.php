<?php


namespace Google\Service\DriveLabels;

class GoogleAppsDriveLabelsV2WriteControl extends \Google\Model
{
  
  public $requiredRevisionId;

  
  public function setRequiredRevisionId($requiredRevisionId)
  {
    $this->requiredRevisionId = $requiredRevisionId;
  }
  
  public function getRequiredRevisionId()
  {
    return $this->requiredRevisionId;
  }
}


class_alias(GoogleAppsDriveLabelsV2WriteControl::class, 'Google_Service_DriveLabels_GoogleAppsDriveLabelsV2WriteControl');
