class Content extends Model
{
    protected $fillable = [
        'title','description','type','media_url','user_id'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}