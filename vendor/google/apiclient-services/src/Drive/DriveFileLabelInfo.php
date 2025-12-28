<?php


namespace Google\Service\Drive;

class DriveFileLabelInfo extends \Google\Collection
{
  protected $collection_key = 'labels';
  protected $labelsType = Label::class;
  protected $labelsDataType = 'array';

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(DriveFileLabelInfo::class, 'Google_Service_Drive_DriveFileLabelInfo');
