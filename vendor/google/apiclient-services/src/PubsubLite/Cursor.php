<?php


namespace Google\Service\PubsubLite;

class Cursor extends \Google\Model
{
  
  public $offset;

  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
}


class_alias(Cursor::class, 'Google_Service_PubsubLite_Cursor');
