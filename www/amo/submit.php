<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма заявки</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="/style.css" rel="stylesheet" />
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-file-contract"></i> Форма заявки</h1>
        <p>Статус заявки</p>
    </div>

    <div class="form-container">

<?php

require_once __DIR__.'/vendor/autoload.php';

use AmoCRM\Client\AmoCRMApiClient;
use AmoCRM\Exceptions\AmoCRMApiException;
use AmoCRM\Models\ContactModel;
use AmoCRM\Models\LeadModel;
use AmoCRM\Client\LongLivedAccessToken;
use AmoCRM\Collections\ContactsCollection;
use AmoCRM\Collections\CustomFieldsValuesCollection;
use AmoCRM\Models\CustomFieldsValues\MultitextCustomFieldValuesModel;
use AmoCRM\Models\CustomFieldsValues\ValueCollections\MultitextCustomFieldValueCollection;
use AmoCRM\Models\CustomFieldsValues\ValueModels\MultitextCustomFieldValueModel;
use AmoCRM\Models\CustomFields\CheckboxCustomFieldModel;
// ===========================
//   Безопасные настройки
// ===========================

$accessToken = getenv("AMO_ACCESS_TOKEN");
$redirectUri = getenv("AMO_REDIRECT_URI");
$domainUri = getenv("AMO_DOMAIN_URI");
$fieldID = getenv("AMO_FIELD_ID");
#$fieldID = 1388092;

#$accessToken = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiIsImp0aSI6ImI0N2QyMDVhYjQ3MTc2OWRkNzM4YTM2NWQwYTcyMzk3YmFiZDE4OGZiMGU1NDk3OGYyM2RlNTVjNDI5OWM1Mjc0MTFmMzU2ZTBiZmFkYjBjIn0.eyJhdWQiOiIyNjY4YzA2Mi0xOTY2LTQyZmQtOGMzOS0zYmM5MGE0NGY2ODkiLCJqdGkiOiJiNDdkMjA1YWI0NzE3NjlkZDczOGEzNjVkMGE3MjM5N2JhYmQxODhmYjBlNTQ5NzhmMjNkZTU1YzQyOTljNTI3NDExZjM1NmUwYmZhZGIwYyIsImlhdCI6MTc2NTI2MTUyNCwibmJmIjoxNzY1MjYxNTI0LCJleHAiOjE3NjcxMzkyMDAsInN1YiI6IjEzMjk4MTc0IiwiZ3JhbnRfdHlwZSI6IiIsImFjY291bnRfaWQiOjMyODAyNTk4LCJiYXNlX2RvbWFpbiI6ImFtb2NybS5ydSIsInZlcnNpb24iOjIsInNjb3BlcyI6WyJjcm0iLCJmaWxlcyIsImZpbGVzX2RlbGV0ZSIsIm5vdGlmaWNhdGlvbnMiLCJwdXNoX25vdGlmaWNhdGlvbnMiXSwiaGFzaF91dWlkIjoiOWUxMWQxNjMtNDM3ZC00ODc3LTliYjctNTAxYTljOTBmNzFlIiwidXNlcl9mbGFncyI6MCwiYXBpX2RvbWFpbiI6ImFwaS1iLmFtb2NybS5ydSJ9.eTFhXdkh9qgQw7_Aam6CmZaNvI3qeavPD-L4kfVRgdPDIjMpQuFQpLgRUmh1Sik99CCcyQ9cuaZc0RFTlS0xz7qFOzma9XTZMRwHOWt7Tf0J2iYxEzhcUhvWEz031LkrJzKhvx3NtcdhfKHjeo7_fuk7Kl3tVvGr_hr6FmHio8klR4qW1mDh7Bzt4258abb5PqY_WklxczUpLWGqnDKiC3qzE2WFtsU_K-cMz9JnuX-YZcLH_B8jr74YhYYdB9RBddh0SGDcH09IXGBZjxKMFjeOOQoR82TfO8N3NNXZadpIWfj1djT0g5VcHm6GszME2UTcjd7qaKBQyRT35Ybh0w';
#$redirectUri = 'https://localhost';
#$domainUri = 'diominkirill.amocrm.ru';

if (!$accessToken || !$redirectUri) {
    echo "<h2>Ошибка конфигурации: отсутствуют переменные окружения.</h2>";
    exit;
}

// ===========================
//   Получение данных формы
// ===========================

$name       = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
$email      = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$phone      = preg_replace('/[^0-9+]/', '', $_POST['phone'] ?? '');
$price      = floatval($_POST['price'] ?? 0);
$timeOnPage = intval($_POST['time_on_page'] ?? 0);

// Валидация
if (empty($name) || !$email || empty($phone) || $price <= 0) {
    echo "<h2>Ошибка: заполните все поля корректно.</h2>";
} else {

    // ===========================
    //   Инициализация клиента
    // ===========================
   try {
    	$apiClient = new AmoCRMApiClient();
    	$longToken = new LongLivedAccessToken($accessToken);

    	$apiClient
        	->setAccessToken($longToken)
        ->setAccountBaseDomain($domainUri);
    } catch (AmoCRMApiException $e) {
        error_log("Ошибка подключения к AmoCRM: " . $e->getMessage());
        echo "<h2>Ошибка при подключении к AmoCRM</h2>";
        exit;
    }

    // ===========================
    //   Создание контакта
    // ===========================

    $contact = new ContactModel();
    $contact->setName($name);

    $fields = new CustomFieldsValuesCollection();

    $emailField = (new MultitextCustomFieldValuesModel())
        ->setFieldCode('EMAIL')
        ->setValues(
            (new MultitextCustomFieldValueCollection())
                ->add(
                    (new MultitextCustomFieldValueModel())
                        ->setEnum('WORK')
                        ->setValue($email)
                )
        );

    $phoneField = (new MultitextCustomFieldValuesModel())
        ->setFieldCode('PHONE')
        ->setValues(
            (new MultitextCustomFieldValueCollection())
                ->add(
                    (new MultitextCustomFieldValueModel())
                        ->setEnum('WORKDD')
                        ->setValue($phone)
                )
        );



    $isLongTime = $timeOnPage >= 30;

    $customField = \AmoCRM\Models\CustomFieldsValues\Factories\CustomFieldValuesModelFactory::createModel([
    'field_id' => $fieldID,
    'field_type' => \AmoCRM\Models\CustomFields\CustomFieldModel::TYPE_CHECKBOX,
    'values' => [['value' => $isLongTime ? true : false]]
    ]);

    $fields->add($emailField);
    $fields->add($phoneField);
    $fields->add($customField);

     $contact->setCustomFieldsValues($fields);

    try {
        $contactModel = $apiClient->contacts()->addOne($contact);
    } catch (AmoCRMApiException $e) {
        error_log("Ошибка создания контакта: " . $e->getMessage());
        echo "<h2>Ошибка при создании контакта</h2>";
        exit;
    }

    $contactId = $contact->getId();

    // ===========================
    //   Создание сделки
    // ===========================

    $lead = new LeadModel();
    $lead->setName("Заявка с сайта от {$name}")
         ->setPrice($price)
         ->setContacts(
             (new ContactsCollection())
                 ->add(
                     (new ContactModel())->setId($contactId)
                 )
         );
try {
        $lead = $apiClient->leads()->addOne($lead);
        echo "<h2>Спасибо! Ваша заявка отправлена.</h2>";
    } catch (AmoCRMApiException $e) {
        error_log("Ошибка создания сделки: " . $e->getMessage());
        echo "<h2>Не удалось создать заявку.</h2>";
    }
}
?>

        <button onclick="window.history.back()" class="submit-btn">
            Вернуться назад
        </button>

    </div>
</div>
</body>
</html>
