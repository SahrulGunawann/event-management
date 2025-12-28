<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Range extends \Google\Model
{
  
  public $end;
  
  public $start;

  
  public function setEnd($end)
  {
    $this->end = $end;
  }
  
  public function getEnd()
  {
    return $this->end;
  }
  
  public function setStart($start)
  {
    $this->start = $start;
  }
  
  public function getStart()
  {
    return $this->start;
  }
}


class_alias(GooglePrivacyDlpV2Range::class, 'Google_Service_DLP_GooglePrivacyDlpV2Range');
