<?php


namespace Google\Service\Docs;

class DeleteContentRangeRequest extends \Google\Model
{
  protected $rangeType = Range::class;
  protected $rangeDataType = '';

  
  public function setRange(Range $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(DeleteContentRangeRequest::class, 'Google_Service_Docs_DeleteContentRangeRequest');
