<?php


namespace Google\Service\YouTube;

class VideoAbuseReportReasonSnippet extends \Google\Collection
{
  protected $collection_key = 'secondaryReasons';
  
  public $label;
  protected $secondaryReasonsType = VideoAbuseReportSecondaryReason::class;
  protected $secondaryReasonsDataType = 'array';

  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setSecondaryReasons($secondaryReasons)
  {
    $this->secondaryReasons = $secondaryReasons;
  }
  
  public function getSecondaryReasons()
  {
    return $this->secondaryReasons;
  }
}


class_alias(VideoAbuseReportReasonSnippet::class, 'Google_Service_YouTube_VideoAbuseReportReasonSnippet');
