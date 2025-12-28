<?php


namespace Google\Service\PagespeedInsights;

class Timing extends \Google\Model
{
  
  public $total;

  public function setTotal($total)
  {
    $this->total = $total;
  }
  public function getTotal()
  {
    return $this->total;
  }
}


class_alias(Timing::class, 'Google_Service_PagespeedInsights_Timing');
