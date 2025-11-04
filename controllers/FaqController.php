<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\httpclient\Client;

class FaqController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // hanya user login
                    ],
                ],
            ],
        ];
    }

    /**
     * Halaman upload FAQ
     */
    public function actionUpload()
    {
        $uploadedFiles = [];
        $errors = [];

        if (Yii::$app->request->isPost) {
            $files = UploadedFile::getInstancesByName('faq_files');
            
            if (!empty($files)) {
                foreach ($files as $file) {
                    // Validasi tipe file
                    $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
                    if (!in_array(strtolower($file->extension), $allowedExtensions)) {
                        $errors[] = "File {$file->name} tidak didukung. Hanya PDF, DOC, DOCX, XLS, XLSX.";
                        continue;
                    }

                    // Validasi ukuran (max 10MB)
                    if ($file->size > 10 * 1024 * 1024) {
                        $errors[] = "File {$file->name} terlalu besar. Maksimal 10MB.";
                        continue;
                    }

                    // Simpan file sementara
                    $uploadPath = Yii::getAlias('@webroot/uploads/faq/');
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, 0777, true);
                    }

                    $fileName = time() . '_' . uniqid() . '.' . $file->extension;
                    $filePath = $uploadPath . $fileName;

                    if ($file->saveAs($filePath)) {
                        // Kirim ke n8n webhook
                        $result = $this->sendToN8nWebhook($filePath, $file->name);
                        
                        if ($result['success']) {
                            $uploadedFiles[] = $file->name;
                            
                            // Hapus file setelah berhasil dikirim (optional)
                            // unlink($filePath);
                        } else {
                            $errors[] = "Gagal mengirim {$file->name} ke n8n: " . $result['message'];
                        }
                    } else {
                        $errors[] = "Gagal menyimpan file {$file->name}";
                    }
                }

                if (!empty($uploadedFiles)) {
                    Yii::$app->session->setFlash('success', 
                        'Berhasil mengupload ' . count($uploadedFiles) . ' file FAQ ke sistem RAG.');
                }
                
                if (!empty($errors)) {
                    Yii::$app->session->setFlash('error', implode('<br>', $errors));
                }

                return $this->refresh();
            } else {
                Yii::$app->session->setFlash('error', 'Silakan pilih file untuk diupload.');
            }
        }

        return $this->render('upload');
    }

    /**
     * Kirim file ke n8n webhook untuk RAG processing
     */
    protected function sendToN8nWebhook($filePath, $originalName)
    {
        try {
            $client = new Client();
            
            // Ganti dengan URL webhook n8n Anda
            $webhookUrl = 'https://your-n8n-instance.com/webhook/faq-rag-upload';
            
            $response = $client->createRequest()
                ->setMethod('POST')
                ->setUrl($webhookUrl)
                ->addFile('file', $filePath)
                ->setData([
                    'filename' => $originalName,
                    'uploaded_by' => Yii::$app->user->identity->username ?? 'admin',
                    'upload_time' => date('Y-m-d H:i:s'),
                    'source' => 'PPID Admin Dashboard',
                ])
                ->send();

            if ($response->isOk) {
                Yii::info("File {$originalName} berhasil dikirim ke n8n RAG", __METHOD__);
                return [
                    'success' => true,
                    'message' => 'File berhasil diproses',
                    'response' => $response->data
                ];
            } else {
                Yii::error("Gagal mengirim {$originalName} ke n8n: " . $response->content, __METHOD__);
                return [
                    'success' => false,
                    'message' => $response->content
                ];
            }
        } catch (\Exception $e) {
            Yii::error("Error mengirim file ke n8n: " . $e->getMessage(), __METHOD__);
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * List FAQ yang sudah diupload (dari Supabase)
     */
    public function actionIndex()
    {
        // TODO: Fetch dari Supabase API untuk menampilkan list FAQ
        // Untuk sementara render view kosong
        return $this->render('index');
    }
}
