    public function test_registration_is_stored_in_database(): void
    {
        $this->post(route('registro.enviar'), [
            'name' => 'Usuario Prueba',
            'email' => 'registro.pipeline@tuxtla.tecnm.mx',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(
            Usuario::where('correo', 'registro.pipeline@tuxtla.tecnm.mx')->exists()
        );
    }