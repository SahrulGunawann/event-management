<?php


namespace Google\Service\Docs;

class DeleteParagraphBulletsRequest extends \Google\Model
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


class_alias(DeleteParagraphBulletsRequest::class, 'Google_Service_Docs_DeleteParagraphBulletsRequest');
