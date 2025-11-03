<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Creagia\LaravelSignPad\Concerns\RequiresSignature;
use Creagia\LaravelSignPad\Contracts\CanBeSigned;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Image extends Model implements CanBeSigned
{
    //
    use RequiresSignature, HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'user_id',
        'file_number',
        'signature',
        'signature_date',
        'signature_path',
        'file_number',
        'customer_name',
        'job_title',
        'proposal_date',
        'payment_received',
        'image_1',
        'image_2',
        'image_3',
        'image_4',
        'image_5',
        'image_6',
        'image_7',
        'image_8',
        'image_9',
        'image_10',
        'image_11',
        'image_12',
        'image_13',
        'image_14',
        'image_15',
         'address_street',
        'city_state_zip',
         'job_description',
        'job_correction',
        'estimate',
        'total_cost',
        'created_at',
        'updated_at',
        'path'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getSignatureRoute(): string
    {
        return route('signature.save', ['id' => $this->id]);
    }

    public function getSignatureImagePath()
    {
        return $this->signature_path ? Storage::url($this->signature_path) : null;
    }

    public function saveSignature($signatureData)
    {
        $signaturePath = 'public/signatures/' . $this->id . '.png';
        $imageData = explode(',', $signatureData)[1];
        $imageData = base64_decode($imageData);
        Storage::put($signaturePath, $imageData);
        $this->signature_path = $signaturePath;
        return $this->save();
    }

}


// To get all images for a user
        // $user = User::find(1);
        // $images = $user->images;

// To get the user who uploaded a specific image
        // $image = Image::find(1);
        // $user = $image->user;
