<?php


namespace Google\Service\Forms;

class RowQuestion extends \Google\Model
{
  
  public $title;

  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(RowQuestion::class, 'Google_Service_Forms_RowQuestion');
