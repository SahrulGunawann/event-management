<?php


namespace Google\Service\ToolResults;

class TestIssue extends \Google\Model
{
  
  public const CATEGORY_unspecifiedCategory = 'unspecifiedCategory';
  
  public const CATEGORY_common = 'common';
  
  public const CATEGORY_robo = 'robo';
  
  public const SEVERITY_unspecifiedSeverity = 'unspecifiedSeverity';
  
  public const SEVERITY_info = 'info';
  
  public const SEVERITY_suggestion = 'suggestion';
  
  public const SEVERITY_warning = 'warning';
  
  public const SEVERITY_severe = 'severe';
  
  public const TYPE_unspecifiedType = 'unspecifiedType';
  
  public const TYPE_fatalException = 'fatalException';
  
  public const TYPE_nativeCrash = 'nativeCrash';
  
  public const TYPE_anr = 'anr';
  
  public const TYPE_unusedRoboDirective = 'unusedRoboDirective';
  
  public const TYPE_compatibleWithOrchestrator = 'compatibleWithOrchestrator';
  
  public const TYPE_launcherActivityNotFound = 'launcherActivityNotFound';
  
  public const TYPE_startActivityNotFound = 'startActivityNotFound';
  
  public const TYPE_incompleteRoboScriptExecution = 'incompleteRoboScriptExecution';
  
  public const TYPE_completeRoboScriptExecution = 'completeRoboScriptExecution';
  
  public const TYPE_failedToInstall = 'failedToInstall';
  
  public const TYPE_availableDeepLinks = 'availableDeepLinks';
  
  public const TYPE_nonSdkApiUsageViolation = 'nonSdkApiUsageViolation';
  
  public const TYPE_nonSdkApiUsageReport = 'nonSdkApiUsageReport';
  
  public const TYPE_encounteredNonAndroidUiWidgetScreen = 'encounteredNonAndroidUiWidgetScreen';
  
  public const TYPE_encounteredLoginScreen = 'encounteredLoginScreen';
  
  public const TYPE_performedGoogleLogin = 'performedGoogleLogin';
  
  public const TYPE_iosException = 'iosException';
  
  public const TYPE_iosCrash = 'iosCrash';
  
  public const TYPE_performedMonkeyActions = 'performedMonkeyActions';
  
  public const TYPE_usedRoboDirective = 'usedRoboDirective';
  
  public const TYPE_usedRoboIgnoreDirective = 'usedRoboIgnoreDirective';
  
  public const TYPE_insufficientCoverage = 'insufficientCoverage';
  
  public const TYPE_inAppPurchases = 'inAppPurchases';
  
  public const TYPE_crashDialogError = 'crashDialogError';
  
  public const TYPE_uiElementsTooDeep = 'uiElementsTooDeep';
  
  public const TYPE_blankScreen = 'blankScreen';
  
  public const TYPE_overlappingUiElements = 'overlappingUiElements';
  
  public const TYPE_unityException = 'unityException';
  
  public const TYPE_deviceOutOfMemory = 'deviceOutOfMemory';
  
  public const TYPE_logcatCollectionError = 'logcatCollectionError';
  
  public const TYPE_detectedAppSplashScreen = 'detectedAppSplashScreen';
  
  public const TYPE_assetIssue = 'assetIssue';
  
  public $category;
  
  public $errorMessage;
  
  public $severity;
  protected $stackTraceType = StackTrace::class;
  protected $stackTraceDataType = '';
  
  public $type;
  protected $warningType = Any::class;
  protected $warningDataType = '';

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setStackTrace(StackTrace $stackTrace)
  {
    $this->stackTrace = $stackTrace;
  }
  
  public function getStackTrace()
  {
    return $this->stackTrace;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWarning(Any $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(TestIssue::class, 'Google_Service_ToolResults_TestIssue');
