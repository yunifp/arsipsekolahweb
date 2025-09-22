<div class="content-wrapper">

	<!-- Isi Kontent -->
	<section class="content container-fluid">
		
		<div class="row">
			<div class="col-md-12">
				
				<form action="<?php echo base_url('Nilai/update_nilai') ?>" method="post" class="form-horizontal">
					<div class="box box-solid">
						<div class="box-body">
							<input type="hidden" name="id" value="<?php echo $detail['id'] ?>">
							<div class="form-group">
				        		
				        		<div class="col-md-7">
				        			
				                      
				        		</div>
				        	</div>
				        	<div class="form-group">
				        		<label for="kelas" class="control-label col-md-3">Kelas :</label>
				        		<div class="col-md-3">
				        			 <select name="kelas" id="kelas" class="form-control">
				        			 	<option value="<?php echo $detail['kelas'] ?>"><?php echo $detail['kelas'] ?></option>
				                        <option value="Kelas 7">Kelas 7</option>   
				                        <option value="Kelas 8">Kelas 8</option>
				                        <option value="Kelas 9">Kelas 9</option>      
				                    </select>
				        		</div>
				                <div class="col-md-3">
				                    <select name="kode" id="kode" class="form-control">
				                    	<option value="<?php echo $detail['kode'] ?>"><?php echo $detail['kode'] ?></option>
				                        <option value="A">A</option>   
				                        <option value="B">B</option>
				                        <option value="C">C</option>  
										<option value="-">E</option> 
										<option value="-">F</option> 
										<option value="-">G</option>   
										<option value="-">-</option>    
				                    </select>
				                </div>
				        	</div>
				        	<div class="form-group">
				        		<label for="semester" class="control-label col-md-3">Semester :</label>
				        		<div class="col-md-7">
				        			<select name="semester" id="semester" class="form-control">
				        				<option value="<?php echo $detail['semester'] ?>"><?php echo $detail['semester'] ?></option>
				                        <option value="1 (Satu)">1 (Satu)</option>   
				                        <option value="2 (Dua)">2 (Dua)</option>      
				                    </select>
				        		</div>
				        	</div>
				            <div class="form-group">
				                <label for="tahun_ajaran" class="control-label col-md-3">Tahun Ajaran :</label>
				                <div class="col-md-7">
				                    <input type="text" class="form-control" name="tahun_ajaran" id="tahun_ajaran" value="<?php echo $detail['tahun_ajaran'] ?>" autocomplete="off" required>
				                </div>
				            </div>
				            <div class="form-group">
				                <label for="guru" class="control-label col-md-3">Wali Kelas :</label>
				                <div class="col-md-7">
				                     <input type="text" class="form-control" name="guru" id="guru" value="<?php echo $detail['guru'] ?>" autocomplete="off" required>
				                </div>
				            </div>
				        	<div class="form-group">
				        		<label for="berkas" class="control-label col-md-3">Upload Nilai :</label>
				        		<div class="col-md-7">
				        			 <input type="text" class="form-control" name="berkas" id="berkas" value="<?php echo $detail['berkas'] ?>" autocomplete="off" readonly>
				        		</div>
				        	</div>
				        	<div class="form-group">
				        		<label for="" class="control-label col-md-3"></label>
				        		<div class="col-md-8">
				        			<button type="submit" name="submit" class="btn btn-flat btn-success"><i class="fas fa-sync"></i> UPDATE</button>
				        		</div>
				        	</div>
						</div>
					</div>
				</form>
					
			</div>
		</div>

	</section>
	<!-- Akhir isi Kontent -->
</div>








