<?php


namespace Google\Service\AlertCenter;

class Attachment extends \Google\Model
{
  protected $csvType = Csv::class;
  protected $csvDataType = '';

  
  public function setCsv(Csv $csv)
  {
    $this->csv = $csv;
  }
  
  public function getCsv()
  {
    return $this->csv;
  }
}


class_alias(Attachment::class, 'Google_Service_AlertCenter_Attachment');
