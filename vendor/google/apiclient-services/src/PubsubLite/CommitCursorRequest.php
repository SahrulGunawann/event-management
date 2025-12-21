<?php


namespace Google\Service\PubsubLite;

class CommitCursorRequest extends \Google\Model
{
  protected $cursorType = Cursor::class;
  protected $cursorDataType = '';
  
  public $partition;

  
  public function setCursor(Cursor $cursor)
  {
    $this->cursor = $cursor;
  }
  
  public function getCursor()
  {
    return $this->cursor;
  }
  
  public function setPartition($partition)
  {
    $this->partition = $partition;
  }
  
  public function getPartition()
  {
    return $this->partition;
  }
}


class_alias(CommitCursorRequest::class, 'Google_Service_PubsubLite_CommitCursorRequest');
