<?php


namespace Google\Service\YouTube;

class VideoProcessingDetails extends \Google\Model
{
  public const PROCESSING_FAILURE_REASON_uploadFailed = 'uploadFailed';
  public const PROCESSING_FAILURE_REASON_transcodeFailed = 'transcodeFailed';
  public const PROCESSING_FAILURE_REASON_streamingFailed = 'streamingFailed';
  public const PROCESSING_FAILURE_REASON_other = 'other';
  public const PROCESSING_STATUS_processing = 'processing';
  public const PROCESSING_STATUS_succeeded = 'succeeded';
  public const PROCESSING_STATUS_failed = 'failed';
  public const PROCESSING_STATUS_terminated = 'terminated';
  
  public $editorSuggestionsAvailability;
  
  public $fileDetailsAvailability;
  
  public $processingFailureReason;
  
  public $processingIssuesAvailability;
  protected $processingProgressType = VideoProcessingDetailsProcessingProgress::class;
  protected $processingProgressDataType = '';
  
  public $processingStatus;
  
  public $tagSuggestionsAvailability;
  
  public $thumbnailsAvailability;

  
  public function setEditorSuggestionsAvailability($editorSuggestionsAvailability)
  {
    $this->editorSuggestionsAvailability = $editorSuggestionsAvailability;
  }
  
  public function getEditorSuggestionsAvailability()
  {
    return $this->editorSuggestionsAvailability;
  }
  
  public function setFileDetailsAvailability($fileDetailsAvailability)
  {
    $this->fileDetailsAvailability = $fileDetailsAvailability;
  }
  
  public function getFileDetailsAvailability()
  {
    return $this->fileDetailsAvailability;
  }
  
  public function setProcessingFailureReason($processingFailureReason)
  {
    $this->processingFailureReason = $processingFailureReason;
  }
  
  public function getProcessingFailureReason()
  {
    return $this->processingFailureReason;
  }
  
  public function setProcessingIssuesAvailability($processingIssuesAvailability)
  {
    $this->processingIssuesAvailability = $processingIssuesAvailability;
  }
  
  public function getProcessingIssuesAvailability()
  {
    return $this->processingIssuesAvailability;
  }
  
  public function setProcessingProgress(VideoProcessingDetailsProcessingProgress $processingProgress)
  {
    $this->processingProgress = $processingProgress;
  }
  
  public function getProcessingProgress()
  {
    return $this->processingProgress;
  }
  
  public function setProcessingStatus($processingStatus)
  {
    $this->processingStatus = $processingStatus;
  }
  
  public function getProcessingStatus()
  {
    return $this->processingStatus;
  }
  
  public function setTagSuggestionsAvailability($tagSuggestionsAvailability)
  {
    $this->tagSuggestionsAvailability = $tagSuggestionsAvailability;
  }
  
  public function getTagSuggestionsAvailability()
  {
    return $this->tagSuggestionsAvailability;
  }
  
  public function setThumbnailsAvailability($thumbnailsAvailability)
  {
    $this->thumbnailsAvailability = $thumbnailsAvailability;
  }
  
  public function getThumbnailsAvailability()
  {
    return $this->thumbnailsAvailability;
  }
}


class_alias(VideoProcessingDetails::class, 'Google_Service_YouTube_VideoProcessingDetails');
