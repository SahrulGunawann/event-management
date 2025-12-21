<?php


namespace Google\Service\Walletobjects;

class InfoModuleData extends \Google\Collection
{
  protected $collection_key = 'labelValueRows';
  protected $labelValueRowsType = LabelValueRow::class;
  protected $labelValueRowsDataType = 'array';
  
  public $showLastUpdateTime;

  
  public function setLabelValueRows($labelValueRows)
  {
    $this->labelValueRows = $labelValueRows;
  }
  
  public function getLabelValueRows()
  {
    return $this->labelValueRows;
  }
  
  public function setShowLastUpdateTime($showLastUpdateTime)
  {
    $this->showLastUpdateTime = $showLastUpdateTime;
  }
  
  public function getShowLastUpdateTime()
  {
    return $this->showLastUpdateTime;
  }
}


class_alias(InfoModuleData::class, 'Google_Service_Walletobjects_InfoModuleData');
