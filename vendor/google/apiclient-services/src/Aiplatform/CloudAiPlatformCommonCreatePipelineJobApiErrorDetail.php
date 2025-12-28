<?php


namespace Google\Service\Aiplatform;

class CloudAiPlatformCommonCreatePipelineJobApiErrorDetail extends \Google\Model
{
  
  public const ERROR_CAUSE_ERROR_CAUSE_UNSPECIFIED = 'ERROR_CAUSE_UNSPECIFIED';
  
  public const ERROR_CAUSE_INVALID_PIPELINE_SPEC_FORMAT = 'INVALID_PIPELINE_SPEC_FORMAT';
  
  public const ERROR_CAUSE_INVALID_PIPELINE_SPEC = 'INVALID_PIPELINE_SPEC';
  
  public const ERROR_CAUSE_INVALID_DEPLOYMENT_CONFIG = 'INVALID_DEPLOYMENT_CONFIG';
  
  public const ERROR_CAUSE_INVALID_DEPLOYMENT_SPEC = 'INVALID_DEPLOYMENT_SPEC';
  
  public const ERROR_CAUSE_INVALID_INSTANCE_SCHEMA = 'INVALID_INSTANCE_SCHEMA';
  
  public const ERROR_CAUSE_INVALID_CUSTOM_JOB = 'INVALID_CUSTOM_JOB';
  
  public const ERROR_CAUSE_INVALID_CONTAINER_SPEC = 'INVALID_CONTAINER_SPEC';
  
  public const ERROR_CAUSE_INVALID_NOTIFICATION_EMAIL_SETUP = 'INVALID_NOTIFICATION_EMAIL_SETUP';
  
  public const ERROR_CAUSE_INVALID_SERVICE_ACCOUNT_SETUP = 'INVALID_SERVICE_ACCOUNT_SETUP';
  
  public const ERROR_CAUSE_INVALID_KMS_SETUP = 'INVALID_KMS_SETUP';
  
  public const ERROR_CAUSE_INVALID_NETWORK_SETUP = 'INVALID_NETWORK_SETUP';
  
  public const ERROR_CAUSE_INVALID_PIPELINE_TASK_SPEC = 'INVALID_PIPELINE_TASK_SPEC';
  
  public const ERROR_CAUSE_INVALID_PIPELINE_TASK_ARTIFACT = 'INVALID_PIPELINE_TASK_ARTIFACT';
  
  public const ERROR_CAUSE_INVALID_IMPORTER_SPEC = 'INVALID_IMPORTER_SPEC';
  
  public const ERROR_CAUSE_INVALID_RESOLVER_SPEC = 'INVALID_RESOLVER_SPEC';
  
  public const ERROR_CAUSE_INVALID_RUNTIME_PARAMETERS = 'INVALID_RUNTIME_PARAMETERS';
  
  public const ERROR_CAUSE_CLOUD_API_NOT_ENABLED = 'CLOUD_API_NOT_ENABLED';
  
  public const ERROR_CAUSE_INVALID_GCS_INPUT_URI = 'INVALID_GCS_INPUT_URI';
  
  public const ERROR_CAUSE_INVALID_GCS_OUTPUT_URI = 'INVALID_GCS_OUTPUT_URI';
  
  public const ERROR_CAUSE_INVALID_COMPONENT_SPEC = 'INVALID_COMPONENT_SPEC';
  
  public const ERROR_CAUSE_INVALID_DAG_OUTPUTS_SPEC = 'INVALID_DAG_OUTPUTS_SPEC';
  
  public const ERROR_CAUSE_INVALID_DAG_SPEC = 'INVALID_DAG_SPEC';
  
  public const ERROR_CAUSE_INSUFFICIENT_QUOTA = 'INSUFFICIENT_QUOTA';
  
  public const ERROR_CAUSE_INTERNAL = 'INTERNAL';
  
  public $errorCause;
  
  public $publicMessage;

  
  public function setErrorCause($errorCause)
  {
    $this->errorCause = $errorCause;
  }
  
  public function getErrorCause()
  {
    return $this->errorCause;
  }
  
  public function setPublicMessage($publicMessage)
  {
    $this->publicMessage = $publicMessage;
  }
  
  public function getPublicMessage()
  {
    return $this->publicMessage;
  }
}


class_alias(CloudAiPlatformCommonCreatePipelineJobApiErrorDetail::class, 'Google_Service_Aiplatform_CloudAiPlatformCommonCreatePipelineJobApiErrorDetail');
