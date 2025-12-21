<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TableLocation extends \Google\Model
{
  
  public $rowIndex;

  
  public function setRowIndex($rowIndex)
  {
    $this->rowIndex = $rowIndex;
  }
  
  public function getRowIndex()
  {
    return $this->rowIndex;
  }
}


class_alias(GooglePrivacyDlpV2TableLocation::class, 'Google_Service_DLP_GooglePrivacyDlpV2TableLocation');
