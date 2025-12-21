<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2HybridFindingDetails extends \Google\Model
{
  protected $containerDetailsType = GooglePrivacyDlpV2Container::class;
  protected $containerDetailsDataType = '';
  
  public $fileOffset;
  
  public $labels;
  
  public $rowOffset;
  protected $tableOptionsType = GooglePrivacyDlpV2TableOptions::class;
  protected $tableOptionsDataType = '';

  
  public function setContainerDetails(GooglePrivacyDlpV2Container $containerDetails)
  {
    $this->containerDetails = $containerDetails;
  }
  
  public function getContainerDetails()
  {
    return $this->containerDetails;
  }
  
  public function setFileOffset($fileOffset)
  {
    $this->fileOffset = $fileOffset;
  }
  
  public function getFileOffset()
  {
    return $this->fileOffset;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setRowOffset($rowOffset)
  {
    $this->rowOffset = $rowOffset;
  }
  
  public function getRowOffset()
  {
    return $this->rowOffset;
  }
  
  public function setTableOptions(GooglePrivacyDlpV2TableOptions $tableOptions)
  {
    $this->tableOptions = $tableOptions;
  }
  
  public function getTableOptions()
  {
    return $this->tableOptions;
  }
}


class_alias(GooglePrivacyDlpV2HybridFindingDetails::class, 'Google_Service_DLP_GooglePrivacyDlpV2HybridFindingDetails');
