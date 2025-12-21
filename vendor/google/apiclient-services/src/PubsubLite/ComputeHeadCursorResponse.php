<?php


namespace Google\Service\PubsubLite;

class ComputeHeadCursorResponse extends \Google\Model
{
  protected $headCursorType = Cursor::class;
  protected $headCursorDataType = '';

  
  public function setHeadCursor(Cursor $headCursor)
  {
    $this->headCursor = $headCursor;
  }
  
  public function getHeadCursor()
  {
    return $this->headCursor;
  }
}


class_alias(ComputeHeadCursorResponse::class, 'Google_Service_PubsubLite_ComputeHeadCursorResponse');
