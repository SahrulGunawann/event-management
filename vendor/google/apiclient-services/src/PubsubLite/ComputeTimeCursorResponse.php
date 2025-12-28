<?php


namespace Google\Service\PubsubLite;

class ComputeTimeCursorResponse extends \Google\Model
{
  protected $cursorType = Cursor::class;
  protected $cursorDataType = '';

  
  public function setCursor(Cursor $cursor)
  {
    $this->cursor = $cursor;
  }
  
  public function getCursor()
  {
    return $this->cursor;
  }
}


class_alias(ComputeTimeCursorResponse::class, 'Google_Service_PubsubLite_ComputeTimeCursorResponse');
