<?php


namespace Google\Service\CloudRedis;

class UserLabels extends \Google\Model
{
  
  public $labels;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
}


class_alias(UserLabels::class, 'Google_Service_CloudRedis_UserLabels');
