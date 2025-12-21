<?php


namespace Google\Service\Walletobjects;

class DateTime extends \Google\Model
{
  
  public $date;

  
  public function setDate($date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
}


class_alias(DateTime::class, 'Google_Service_Walletobjects_DateTime');
